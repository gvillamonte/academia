<?php

require_once __DIR__ . '/curl.controller.php';
require_once __DIR__ . '/admins.controller.php';

class CrudController
{
    public static function slugify(string $text): string
    {
        $text = mb_strtolower(trim($text), 'UTF-8');
        $map = ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n', 'ü' => 'u'];
        $text = strtr($text, $map);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        $text = trim((string) $text, '-');
        return $text !== '' ? $text : 'item-' . time();
    }

    public static function listTable(string $endpoint): array
    {
        $res = CmsCurlController::request($endpoint, 'GET');
        if (isset($res->status) && (int) $res->status === 200 && is_array($res->results)) {
            return $res->results;
        }
        return [];
    }

    /*=============================================
    1. GESTOR DE CATEGORÍAS
    =============================================*/
    public static function handleCategories(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_category') {
            $name = trim((string) ($_POST['name_category'] ?? ''));
            $url = trim((string) ($_POST['url_category'] ?? ''));
            if ($name === '') {
                return ['type' => 'danger', 'text' => 'El nombre de la categoría es obligatorio.'];
            }
            $data = [
                'name_category' => $name,
                'url_category' => $url !== '' ? self::slugify($url) : self::slugify($name),
                'icon_category' => trim((string) ($_POST['icon_category'] ?? 'fas fa-graduation-cap')),
                'description_category' => trim((string) ($_POST['description_category'] ?? '')),
                'status_category' => isset($_POST['status_category']) ? (int) $_POST['status_category'] : 1,
                'date_created_category' => date('Y-m-d'),
            ];
            $res = CmsCurlController::request("categories?token={$token}&table=users&suffix=user", 'POST', $data);
            return self::formatApiResult($res, 'Categoría creada correctamente.');
        }

        if ($action === 'update_category' && !empty($_POST['id_category'])) {
            $id = (int) $_POST['id_category'];
            $name = trim((string) ($_POST['name_category'] ?? ''));
            $url = trim((string) ($_POST['url_category'] ?? ''));
            $data = [
                'name_category' => $name,
                'url_category' => $url !== '' ? self::slugify($url) : self::slugify($name),
                'icon_category' => trim((string) ($_POST['icon_category'] ?? 'fas fa-graduation-cap')),
                'description_category' => trim((string) ($_POST['description_category'] ?? '')),
                'status_category' => isset($_POST['status_category']) ? (int) $_POST['status_category'] : 1,
            ];
            $res = CmsCurlController::request("categories?id={$id}&nameId=id_category&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Categoría actualizada correctamente.');
        }

        if ($action === 'delete_category' && !empty($_POST['id_category'])) {
            $id = (int) $_POST['id_category'];
            $res = CmsCurlController::request("categories?id={$id}&nameId=id_category&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Categoría eliminada correctamente.');
        }

        return null;
    }

    /*=============================================
    2. GESTOR DE SUBCATEGORÍAS
    =============================================*/
    public static function handleSubcategories(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_subcategory' || $action === 'update_subcategory') {
            $name = trim((string) ($_POST['name_subcategory'] ?? ''));
            $categoryId = (int) ($_POST['id_category_subcategory'] ?? 0);
            if ($name === '' || $categoryId <= 0) {
                return ['type' => 'danger', 'text' => 'El nombre y la categoría padre son obligatorios.'];
            }
            $url = trim((string) ($_POST['url_subcategory'] ?? ''));
            $data = [
                'id_category_subcategory' => $categoryId,
                'name_subcategory' => $name,
                'url_subcategory' => $url !== '' ? self::slugify($url) : self::slugify($name),
                'description_subcategory' => trim((string) ($_POST['description_subcategory'] ?? '')),
                'status_subcategory' => isset($_POST['status_subcategory']) ? (int) $_POST['status_subcategory'] : 1,
            ];

            if ($action === 'create_subcategory') {
                $data['date_created_subcategory'] = date('Y-m-d');
                $res = CmsCurlController::request("subcategories?token={$token}&table=users&suffix=user", 'POST', $data);
                return self::formatApiResult($res, 'Subcategoría creada correctamente.');
            }

            $id = (int) ($_POST['id_subcategory'] ?? 0);
            $res = CmsCurlController::request("subcategories?id={$id}&nameId=id_subcategory&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Subcategoría actualizada correctamente.');
        }

        if ($action === 'delete_subcategory' && !empty($_POST['id_subcategory'])) {
            $id = (int) $_POST['id_subcategory'];
            $res = CmsCurlController::request("subcategories?id={$id}&nameId=id_subcategory&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Subcategoría eliminada correctamente.');
        }

        return null;
    }

    /*=============================================
    3. GESTOR DE INSTRUCTORES
    =============================================*/
    public static function handleInstructors(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_instructor' || $action === 'update_instructor') {
            $name = trim((string) ($_POST['name_instructor'] ?? ''));
            $lastname = trim((string) ($_POST['lastname_instructor'] ?? ''));
            $email = trim((string) ($_POST['email_instructor'] ?? ''));

            if ($name === '' || $lastname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ['type' => 'danger', 'text' => 'Nombres, apellidos y un correo electrónico válido son obligatorios.'];
            }

            $data = [
                'name_instructor' => $name,
                'lastname_instructor' => $lastname,
                'email_instructor' => $email,
                'cip_code_instructor' => trim((string) ($_POST['cip_code_instructor'] ?? '')),
                'specialty_instructor' => trim((string) ($_POST['specialty_instructor'] ?? 'Ingeniería')),
                'phone_instructor' => trim((string) ($_POST['phone_instructor'] ?? '')),
                'bio_instructor' => trim((string) ($_POST['bio_instructor'] ?? '')),
                'photo_instructor' => trim((string) ($_POST['photo_instructor'] ?? '/views/assets/img/instructor1.jpg')),
                'status_instructor' => isset($_POST['status_instructor']) ? (int) $_POST['status_instructor'] : 1,
            ];

            if ($action === 'create_instructor') {
                $data['date_created_instructor'] = date('Y-m-d');
                $res = CmsCurlController::request("instructors?token={$token}&table=users&suffix=user", 'POST', $data);
                return self::formatApiResult($res, 'Instructor registrado correctamente.');
            }

            $id = (int) ($_POST['id_instructor'] ?? 0);
            $res = CmsCurlController::request("instructors?id={$id}&nameId=id_instructor&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Instructor actualizado correctamente.');
        }

        if ($action === 'delete_instructor' && !empty($_POST['id_instructor'])) {
            $id = (int) $_POST['id_instructor'];
            $res = CmsCurlController::request("instructors?id={$id}&nameId=id_instructor&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Instructor eliminado correctamente.');
        }

        return null;
    }

    /*=============================================
    4. GESTOR DE CURSOS
    =============================================*/
    public static function handleCourses(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_course' || $action === 'update_course') {
            $title = trim((string) ($_POST['title_course'] ?? ''));
            if ($title === '') {
                return ['type' => 'danger', 'text' => 'El título del curso es obligatorio.'];
            }
            $url = trim((string) ($_POST['url_course'] ?? ''));
            $discount = trim((string) ($_POST['discount_price_course'] ?? ''));
            $subcatId = (int) ($_POST['id_subcategory_course'] ?? 0);
            $instructorId = (int) ($_POST['id_instructor_course'] ?? 0);
            $instructorName = trim((string) ($_POST['instructor_course'] ?? 'Docente CIP'));

            if ($instructorId > 0) {
                $instRes = CmsCurlController::request('instructors?linkTo=id_instructor&equalTo=' . $instructorId, 'GET');
                if (isset($instRes->status) && (int) $instRes->status === 200 && !empty($instRes->results[0])) {
                    $inst = $instRes->results[0];
                    $instructorName = trim(($inst->name_instructor ?? '') . ' ' . ($inst->lastname_instructor ?? ''));
                }
            }

            $data = [
                'id_category_course' => (int) ($_POST['id_category_course'] ?? 1),
                'title_course' => $title,
                'url_course' => $url !== '' ? self::slugify($url) : self::slugify($title),
                'subtitle_course' => trim((string) ($_POST['subtitle_course'] ?? '')),
                'description_course' => trim((string) ($_POST['description_course'] ?? '')),
                'instructor_course' => $instructorName,
                'level_course' => trim((string) ($_POST['level_course'] ?? 'Principiante')),
                'language_course' => trim((string) ($_POST['language_course'] ?? 'Español')),
                'price_course' => number_format((float) ($_POST['price_course'] ?? 0), 2, '.', ''),
                'image_course' => trim((string) ($_POST['image_course'] ?? '/views/assets/img/course_thumbnail_default_12.jpg')),
                'duration_course' => trim((string) ($_POST['duration_course'] ?? '10:00:00')),
                'rating_course' => number_format((float) ($_POST['rating_course'] ?? 5.0), 1, '.', ''),
                'what_learn_course' => trim((string) ($_POST['what_learn_course'] ?? '')),
                'requirements_course' => trim((string) ($_POST['requirements_course'] ?? '')),
                'status_course' => isset($_POST['status_course']) ? (int) $_POST['status_course'] : 1,
            ];

            if ($subcatId > 0) {
                $data['id_subcategory_course'] = $subcatId;
            }
            if ($instructorId > 0) {
                $data['id_instructor_course'] = $instructorId;
            }
            if ($discount !== '') {
                $data['discount_price_course'] = number_format((float) $discount, 2, '.', '');
            }

            if ($action === 'create_course') {
                $data['lessons_count_course'] = 0;
                $data['students_count_course'] = 0;
                $data['date_created_course'] = date('Y-m-d');
                $res = CmsCurlController::request("courses?token={$token}&table=users&suffix=user", 'POST', $data);
                return self::formatApiResult($res, 'Curso creado correctamente. Ya es visible en el Portal Web.');
            }

            $id = (int) ($_POST['id_course'] ?? 0);
            $res = CmsCurlController::request("courses?id={$id}&nameId=id_course&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Curso actualizado correctamente.');
        }

        if ($action === 'delete_course' && !empty($_POST['id_course'])) {
            $id = (int) $_POST['id_course'];
            $res = CmsCurlController::request("courses?id={$id}&nameId=id_course&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Curso eliminado correctamente.');
        }

        return null;
    }

    /*=============================================
    5. GESTOR DE SECCIONES
    =============================================*/
    public static function handleSections(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_section' || $action === 'update_section') {
            $courseId = (int) ($_POST['id_course_section'] ?? 0);
            $title = trim((string) ($_POST['title_section'] ?? ''));
            if ($courseId <= 0 || $title === '') {
                return ['type' => 'danger', 'text' => 'El curso y el título de la sección son obligatorios.'];
            }

            $data = [
                'id_course_section' => $courseId,
                'title_section' => $title,
                'description_section' => trim((string) ($_POST['description_section'] ?? '')),
                'order_section' => max(1, (int) ($_POST['order_section'] ?? 1)),
                'status_section' => isset($_POST['status_section']) ? (int) $_POST['status_section'] : 1,
            ];

            if ($action === 'create_section') {
                $data['date_created_section'] = date('Y-m-d');
                $res = CmsCurlController::request("sections?token={$token}&table=users&suffix=user", 'POST', $data);
                return self::formatApiResult($res, 'Sección creada correctamente.');
            }

            $id = (int) ($_POST['id_section'] ?? 0);
            $res = CmsCurlController::request("sections?id={$id}&nameId=id_section&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Sección actualizada correctamente.');
        }

        if ($action === 'delete_section' && !empty($_POST['id_section'])) {
            $id = (int) $_POST['id_section'];
            $res = CmsCurlController::request("sections?id={$id}&nameId=id_section&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Sección eliminada correctamente.');
        }

        return null;
    }

    /*=============================================
    6. GESTOR DE LECCIONES
    =============================================*/
    public static function handleLessons(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_lesson' || $action === 'update_lesson') {
            $courseId = (int) ($_POST['id_course_lesson'] ?? 0);
            $sectionId = (int) ($_POST['id_section_lesson'] ?? 0);
            $sectionTitle = trim((string) ($_POST['section_lesson'] ?? ''));
            $title = trim((string) ($_POST['title_lesson'] ?? ''));

            if ($courseId <= 0 || $title === '') {
                return ['type' => 'danger', 'text' => 'El curso y el título de la lección son obligatorios.'];
            }

            if ($sectionId > 0) {
                $secRes = CmsCurlController::request('sections?linkTo=id_section&equalTo=' . $sectionId, 'GET');
                if (isset($secRes->status) && (int) $secRes->status === 200 && !empty($secRes->results[0])) {
                    $sectionTitle = (string) ($secRes->results[0]->title_section ?? $sectionTitle);
                }
            }
            if ($sectionTitle === '') {
                $sectionTitle = 'Módulo 1: Introducción';
            }

            $data = [
                'id_course_lesson' => $courseId,
                'section_lesson' => $sectionTitle,
                'title_lesson' => $title,
                'type_lesson' => trim((string) ($_POST['type_lesson'] ?? 'video')),
                'duration_lesson' => trim((string) ($_POST['duration_lesson'] ?? '00:30:00')),
                'video_url_lesson' => trim((string) ($_POST['video_url_lesson'] ?? '')),
                'content_lesson' => trim((string) ($_POST['content_lesson'] ?? '')),
                'is_free_lesson' => isset($_POST['is_free_lesson']) ? (int) $_POST['is_free_lesson'] : 0,
                'order_lesson' => max(1, (int) ($_POST['order_lesson'] ?? 1)),
            ];

            if ($sectionId > 0) {
                $data['id_section_lesson'] = $sectionId;
            }

            if ($action === 'create_lesson') {
                $data['date_created_lesson'] = date('Y-m-d');
                $res = CmsCurlController::request("lessons?token={$token}&table=users&suffix=user", 'POST', $data);
                return self::formatApiResult($res, 'Lección agregada correctamente.');
            }

            $id = (int) ($_POST['id_lesson'] ?? 0);
            $res = CmsCurlController::request("lessons?id={$id}&nameId=id_lesson&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Lección actualizada correctamente.');
        }

        if ($action === 'delete_lesson' && !empty($_POST['id_lesson'])) {
            $id = (int) $_POST['id_lesson'];
            $res = CmsCurlController::request("lessons?id={$id}&nameId=id_lesson&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Lección eliminada correctamente.');
        }

        return null;
    }

    /*=============================================
    7. GESTOR DE ADJUNTOS / RECURSOS
    =============================================*/
    public static function handleAttachments(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_attachment' || $action === 'update_attachment') {
            $courseId = (int) ($_POST['id_course_attachment'] ?? 0);
            $lessonId = (int) ($_POST['id_lesson_attachment'] ?? 0);
            $title = trim((string) ($_POST['title_attachment'] ?? ''));
            $fileUrl = trim((string) ($_POST['file_url_attachment'] ?? ''));
            $fileSize = trim((string) ($_POST['file_size_attachment'] ?? ''));

            if (!empty($_FILES['attachment_file']['name']) && (int) ($_FILES['attachment_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                $origName = (string) $_FILES['attachment_file']['name'];
                $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                $allowedExt = ['pdf', 'zip', 'rar', 'xlsx', 'xls', 'docx', 'doc', 'pptx', 'ppt', 'csv', 'txt', 'png', 'jpg', 'jpeg', 'dwg'];
                if (!in_array($ext, $allowedExt, true)) {
                    return ['type' => 'danger', 'text' => 'Tipo de archivo no permitido (.' . $ext . '). Usa PDF, ZIP, Office, imagen o DWG.'];
                }

                $uploadDir = dirname(__DIR__, 2) . '/web/uploads/attachments';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }
                $safeName = self::slugify(pathinfo($origName, PATHINFO_FILENAME)) . '-' . time() . '.' . $ext;
                $destPath = $uploadDir . '/' . $safeName;
                if (move_uploaded_file($_FILES['attachment_file']['tmp_name'], $destPath)) {
                    $fileUrl = '/uploads/attachments/' . $safeName;
                    $bytes = (int) filesize($destPath);
                    $fileSize = $bytes >= 1048576
                        ? number_format($bytes / 1048576, 2) . ' MB'
                        : number_format(max(1, $bytes / 1024), 0) . ' KB';
                }
            }

            if ($courseId <= 0 || $title === '' || $fileUrl === '') {
                return ['type' => 'danger', 'text' => 'Curso, título y archivo o URL del recurso son obligatorios.'];
            }

            $data = [
                'id_course_attachment' => $courseId,
                'title_attachment' => $title,
                'type_attachment' => trim((string) ($_POST['type_attachment'] ?? 'PDF')),
                'file_url_attachment' => $fileUrl,
                'file_size_attachment' => $fileSize !== '' ? $fileSize : 'Enlace',
                'status_attachment' => isset($_POST['status_attachment']) ? (int) $_POST['status_attachment'] : 1,
            ];

            if ($lessonId > 0) {
                $data['id_lesson_attachment'] = $lessonId;
            }

            if ($action === 'create_attachment') {
                $data['date_created_attachment'] = date('Y-m-d');
                $res = CmsCurlController::request("attachments?token={$token}&table=users&suffix=user", 'POST', $data);
                return self::formatApiResult($res, 'Adjunto / recurso registrado correctamente.');
            }

            $id = (int) ($_POST['id_attachment'] ?? 0);
            $res = CmsCurlController::request("attachments?id={$id}&nameId=id_attachment&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Adjunto actualizado correctamente.');
        }

        if ($action === 'delete_attachment' && !empty($_POST['id_attachment'])) {
            $id = (int) $_POST['id_attachment'];
            $res = CmsCurlController::request("attachments?id={$id}&nameId=id_attachment&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Adjunto eliminado correctamente.');
        }

        return null;
    }

    /*=============================================
    8. GESTOR DE USUARIOS
    =============================================*/
    public static function handleUsers(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_user') {
            $data = [
                'rol_user' => trim((string) ($_POST['rol_user'] ?? 'student')),
                'name_user' => trim((string) ($_POST['name_user'] ?? '')),
                'lastname_user' => trim((string) ($_POST['lastname_user'] ?? '')),
                'email_user' => trim((string) ($_POST['email_user'] ?? '')),
                'password_user' => (string) ($_POST['password_user'] ?? ''),
                'status_user' => 1,
                'date_created_user' => date('Y-m-d'),
            ];
            $cip = trim((string) ($_POST['cip_code_user'] ?? ''));
            if ($cip !== '') {
                $data['cip_code_user'] = $cip;
            }
            $res = CmsCurlController::request('users?register=true&suffix=user', 'POST', $data);
            return self::formatApiResult($res, 'Usuario registrado correctamente.');
        }

        if ($action === 'update_user' && !empty($_POST['id_user'])) {
            $id = (int) $_POST['id_user'];
            $data = [
                'rol_user' => trim((string) ($_POST['rol_user'] ?? 'student')),
                'status_user' => (int) ($_POST['status_user'] ?? 1),
            ];
            $res = CmsCurlController::request("users?id={$id}&nameId=id_user&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Usuario actualizado correctamente.');
        }

        if ($action === 'delete_user' && !empty($_POST['id_user'])) {
            $id = (int) $_POST['id_user'];
            if ($id === (int) ($_SESSION['cms_admin']->id_user ?? 0)) {
                return ['type' => 'warning', 'text' => 'No puedes eliminar tu propia cuenta activa.'];
            }
            $res = CmsCurlController::request("users?id={$id}&nameId=id_user&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Usuario eliminado correctamente.');
        }

        return null;
    }

    /*=============================================
    9. GESTOR DE MATRÍCULAS
    =============================================*/
    public static function handleEnrollments(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_enrollment') {
            $userId = (int) ($_POST['id_user_enrollment'] ?? 0);
            $courseId = (int) ($_POST['id_course_enrollment'] ?? 0);
            if ($userId <= 0 || $courseId <= 0) {
                return ['type' => 'danger', 'text' => 'Selecciona un estudiante y un curso válidos.'];
            }
            $data = [
                'id_user_enrollment' => $userId,
                'id_course_enrollment' => $courseId,
                'price_paid_enrollment' => number_format((float) ($_POST['price_paid_enrollment'] ?? 0), 2, '.', ''),
                'progress_enrollment' => max(0, min(100, (int) ($_POST['progress_enrollment'] ?? 0))),
                'status_enrollment' => trim((string) ($_POST['status_enrollment'] ?? 'Activo')),
                'date_created_enrollment' => date('Y-m-d'),
            ];
            $res = CmsCurlController::request("enrollments?token={$token}&table=users&suffix=user", 'POST', $data);
            return self::formatApiResult($res, 'Matrícula registrada correctamente.');
        }

        if ($action === 'update_enrollment' && !empty($_POST['id_enrollment'])) {
            $id = (int) $_POST['id_enrollment'];
            $progress = max(0, min(100, (int) ($_POST['progress_enrollment'] ?? 0)));
            $status = $progress >= 100 ? 'Finalizado' : trim((string) ($_POST['status_enrollment'] ?? 'Activo'));
            $data = [
                'progress_enrollment' => $progress,
                'status_enrollment' => $status,
            ];
            $res = CmsCurlController::request("enrollments?id={$id}&nameId=id_enrollment&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Matrícula actualizada correctamente.');
        }

        if ($action === 'delete_enrollment' && !empty($_POST['id_enrollment'])) {
            $id = (int) $_POST['id_enrollment'];
            $res = CmsCurlController::request("enrollments?id={$id}&nameId=id_enrollment&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Matrícula eliminada correctamente.');
        }

        return null;
    }

    /*=============================================
    10. GESTOR DE COLEGIADOS CIP
    =============================================*/
    public static function handleColegiados(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_colegiado') {
            $cip = trim((string) ($_POST['cip_code_colegiado'] ?? ''));
            $dni = trim((string) ($_POST['dni_colegiado'] ?? ''));
            $name = trim((string) ($_POST['name_colegiado'] ?? ''));
            $lastname = trim((string) ($_POST['lastname_colegiado'] ?? ''));

            if ($cip === '' || $dni === '' || $name === '' || $lastname === '') {
                return ['type' => 'danger', 'text' => 'Código CIP, DNI, nombres y apellidos son obligatorios.'];
            }

            $lastPay = trim((string) ($_POST['last_payment_date_colegiado'] ?? date('Y-m-d')));
            $validUntil = trim((string) ($_POST['valid_until_colegiado'] ?? date('Y-m-d', strtotime('+6 months'))));
            $discount = max(0, min(100, (int) ($_POST['discount_percent_colegiado'] ?? 20)));

            $data = [
                'cip_code_colegiado' => $cip,
                'dni_colegiado' => $dni,
                'name_colegiado' => $name,
                'lastname_colegiado' => $lastname,
                'email_colegiado' => trim((string) ($_POST['email_colegiado'] ?? '')),
                'chapter_colegiado' => trim((string) ($_POST['chapter_colegiado'] ?? 'Ingeniería Civil')),
                'status_colegiado' => trim((string) ($_POST['status_colegiado'] ?? 'habilitado')),
                'last_payment_date_colegiado' => $lastPay,
                'valid_until_colegiado' => $validUntil,
                'discount_percent_colegiado' => $discount,
                'date_created_colegiado' => date('Y-m-d'),
            ];

            $res = CmsCurlController::request("colegiados?token={$token}&table=users&suffix=user", 'POST', $data);
            return self::formatApiResult($res, 'Colegiado registrado correctamente con ' . $discount . '% de descuento.');
        }

        if ($action === 'update_colegiado' && !empty($_POST['id_colegiado'])) {
            $id = (int) $_POST['id_colegiado'];
            $data = [
                'status_colegiado' => trim((string) ($_POST['status_colegiado'] ?? 'habilitado')),
                'last_payment_date_colegiado' => trim((string) ($_POST['last_payment_date_colegiado'] ?? date('Y-m-d'))),
                'valid_until_colegiado' => trim((string) ($_POST['valid_until_colegiado'] ?? date('Y-m-d', strtotime('+6 months')))),
                'discount_percent_colegiado' => max(0, min(100, (int) ($_POST['discount_percent_colegiado'] ?? 20))),
            ];
            $res = CmsCurlController::request("colegiados?id={$id}&nameId=id_colegiado&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Datos de habilitación y pago del colegiado actualizados.');
        }

        if ($action === 'renew_payment' && !empty($_POST['id_colegiado'])) {
            $id = (int) $_POST['id_colegiado'];
            $today = date('Y-m-d');
            $validUntil = date('Y-m-d', strtotime('+6 months'));
            $data = [
                'status_colegiado' => 'habilitado',
                'last_payment_date_colegiado' => $today,
                'valid_until_colegiado' => $validUntil,
                'discount_percent_colegiado' => 20,
            ];
            $res = CmsCurlController::request("colegiados?id={$id}&nameId=id_colegiado&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, "Pago actualizado al {$today} (habilitado hasta {$validUntil}, 20% de descuento activo).");
        }

        if ($action === 'delete_colegiado' && !empty($_POST['id_colegiado'])) {
            $id = (int) $_POST['id_colegiado'];
            $res = CmsCurlController::request("colegiados?id={$id}&nameId=id_colegiado&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Registro de colegiado eliminado correctamente.');
        }

        return null;
    }

    /*=============================================
    11. GESTOR DE CUPONES Y PROMOCIONES
    =============================================*/
    public static function handleCoupons(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_coupon' || $action === 'update_coupon') {
            $code = strtoupper(trim((string) ($_POST['code_coupon'] ?? '')));
            if ($code === '') {
                return ['type' => 'danger', 'text' => 'El código del cupón es obligatorio.'];
            }

            $data = [
                'code_coupon' => $code,
                'description_coupon' => trim((string) ($_POST['description_coupon'] ?? '')),
                'discount_percent_coupon' => max(1, min(100, (int) ($_POST['discount_percent_coupon'] ?? 10))),
                'valid_from_coupon' => trim((string) ($_POST['valid_from_coupon'] ?? date('Y-m-d'))),
                'valid_until_coupon' => trim((string) ($_POST['valid_until_coupon'] ?? date('Y-m-d', strtotime('+3 months')))),
                'max_uses_coupon' => max(1, (int) ($_POST['max_uses_coupon'] ?? 100)),
                'status_coupon' => isset($_POST['status_coupon']) ? (int) $_POST['status_coupon'] : 1,
            ];

            if ($action === 'create_coupon') {
                $data['uses_count_coupon'] = 0;
                $data['date_created_coupon'] = date('Y-m-d');
                $res = CmsCurlController::request("coupons?token={$token}&table=users&suffix=user", 'POST', $data);
                return self::formatApiResult($res, 'Cupón creado correctamente.');
            }

            $id = (int) ($_POST['id_coupon'] ?? 0);
            $res = CmsCurlController::request("coupons?id={$id}&nameId=id_coupon&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Cupón actualizado correctamente.');
        }

        if ($action === 'delete_coupon' && !empty($_POST['id_coupon'])) {
            $id = (int) $_POST['id_coupon'];
            $res = CmsCurlController::request("coupons?id={$id}&nameId=id_coupon&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Cupón eliminado correctamente.');
        }

        return null;
    }

    /*=============================================
    12. GESTOR DE RESEÑAS Y VALORACIONES
    =============================================*/
    public static function handleReviews(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_review') {
            $courseId = (int) ($_POST['id_course_review'] ?? 0);
            $userId = (int) ($_POST['id_user_review'] ?? 0);
            $comment = trim((string) ($_POST['comment_review'] ?? ''));
            if ($courseId <= 0 || $userId <= 0 || $comment === '') {
                return ['type' => 'danger', 'text' => 'Curso, usuario y comentario son obligatorios.'];
            }
            $data = [
                'id_course_review' => $courseId,
                'id_user_review' => $userId,
                'rating_review' => max(1, min(5, (int) ($_POST['rating_review'] ?? 5))),
                'comment_review' => $comment,
                'status_review' => isset($_POST['status_review']) ? (int) $_POST['status_review'] : 1,
                'date_created_review' => date('Y-m-d'),
            ];
            $res = CmsCurlController::request("reviews?token={$token}&table=users&suffix=user", 'POST', $data);
            return self::formatApiResult($res, 'Reseña registrada correctamente.');
        }

        if ($action === 'update_review' && !empty($_POST['id_review'])) {
            $id = (int) $_POST['id_review'];
            $data = [
                'rating_review' => max(1, min(5, (int) ($_POST['rating_review'] ?? 5))),
                'status_review' => (int) ($_POST['status_review'] ?? 1),
            ];
            $res = CmsCurlController::request("reviews?id={$id}&nameId=id_review&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Estado de la reseña actualizado.');
        }

        if ($action === 'delete_review' && !empty($_POST['id_review'])) {
            $id = (int) $_POST['id_review'];
            $res = CmsCurlController::request("reviews?id={$id}&nameId=id_review&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Reseña eliminada correctamente.');
        }

        return null;
    }

    /*=============================================
    13. GESTOR DE CERTIFICADOS / CONSTANCIAS
    =============================================*/
    public static function handleCertificates(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'create_certificate') {
            $userId = (int) ($_POST['id_user_certificate'] ?? 0);
            $courseId = (int) ($_POST['id_course_certificate'] ?? 0);
            if ($userId <= 0 || $courseId <= 0) {
                return ['type' => 'danger', 'text' => 'Selecciona un estudiante y un curso válidos.'];
            }
            $code = strtoupper(trim((string) ($_POST['code_certificate'] ?? '')));
            if ($code === '') {
                $code = 'CIP-CERT-' . date('Y') . '-' . strtoupper(substr(md5($userId . '-' . $courseId . '-' . microtime(true)), 0, 6));
            }
            $data = [
                'id_user_certificate' => $userId,
                'id_course_certificate' => $courseId,
                'code_certificate' => $code,
                'issue_date_certificate' => trim((string) ($_POST['issue_date_certificate'] ?? date('Y-m-d'))),
                'status_certificate' => trim((string) ($_POST['status_certificate'] ?? 'Emitido')),
                'date_created_certificate' => date('Y-m-d'),
            ];
            $res = CmsCurlController::request("certificates?token={$token}&table=users&suffix=user", 'POST', $data);
            return self::formatApiResult($res, "Certificado {$code} emitido correctamente.");
        }

        if ($action === 'update_certificate' && !empty($_POST['id_certificate'])) {
            $id = (int) $_POST['id_certificate'];
            $data = [
                'status_certificate' => trim((string) ($_POST['status_certificate'] ?? 'Emitido')),
            ];
            $res = CmsCurlController::request("certificates?id={$id}&nameId=id_certificate&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Estado del certificado actualizado.');
        }

        if ($action === 'delete_certificate' && !empty($_POST['id_certificate'])) {
            $id = (int) $_POST['id_certificate'];
            $res = CmsCurlController::request("certificates?id={$id}&nameId=id_certificate&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Certificado eliminado correctamente.');
        }

        return null;
    }

    /*=============================================
    14. GESTOR DE ÓRDENES Y VENTAS
    =============================================*/
    public static function handleOrders(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['crud_action'])) {
            return null;
        }

        $token = urlencode(AdminsController::token());
        $action = $_POST['crud_action'];

        if ($action === 'update_order' && !empty($_POST['id_order'])) {
            $id = (int) $_POST['id_order'];
            $data = [
                'status_order' => trim((string) ($_POST['status_order'] ?? 'PENDING')),
            ];
            $res = CmsCurlController::request("orders?id={$id}&nameId=id_order&token={$token}&table=users&suffix=user", 'PUT', $data);
            return self::formatApiResult($res, 'Estado de la orden actualizado correctamente.');
        }

        if ($action === 'delete_order' && !empty($_POST['id_order'])) {
            $id = (int) $_POST['id_order'];
            $res = CmsCurlController::request("orders?id={$id}&nameId=id_order&token={$token}&table=users&suffix=user", 'DELETE');
            return self::formatApiResult($res, 'Orden eliminada correctamente.');
        }

        return null;
    }

    private static function formatApiResult(object $res, string $successMsg): array
    {
        $status = (int) ($res->status ?? 500);
        if ($status === 200) {
            return ['type' => 'success', 'text' => $successMsg];
        }
        if ($status === 303) {
            unset($_SESSION['cms_admin']);
            return ['type' => 'warning', 'text' => 'Tu token de sesión expiró. Vuelve a iniciar sesión.'];
        }
        $detail = is_string($res->results ?? null) ? $res->results : 'Error al procesar la operación en la API (HTTP ' . $status . ').';
        return ['type' => 'danger', 'text' => $detail];
    }
}
