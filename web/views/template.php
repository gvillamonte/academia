<?php

/*=============================================
Capturar las rutas de la URL
=============================================*/
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$routesArray = array_values(array_filter(explode('/', (string) $requestPath)));

foreach ($routesArray as $key => $value) {
    $routesArray[$key] = preg_replace('/\.php$/', '', urldecode($value));
}

$currentRoute = $routesArray[0] ?? 'home';
$routeParam = $routesArray[1] ?? null;

/*=============================================
Acciones antes de imprimir HTML (login/registro/logout/matrícula)
=============================================*/
if ($currentRoute === 'logout') {
    UsersController::logout();
}

$authAlert = null;
$profileAlert = null;
if ($currentRoute === 'login') {
    $authAlert = UsersController::handleLogin() ?? UsersController::handleForgotPassword();
} elseif ($currentRoute === 'register') {
    $authAlert = UsersController::handleRegister();
} elseif ($currentRoute === 'profile') {
    $profileAlert = UsersController::handleUpdateProfile();
}

/*=============================================
Datos globales consumidos desde la API REST
=============================================*/
$categories = CoursesController::getCategories();
$allCourses = CoursesController::getCourses();
$cartCourses = TemplateController::getCartCourses($allCourses);
$currentUser = $_SESSION['academy_user'] ?? null;
$colegiadoBenefit = ColegiadosController::getUserBenefit(is_object($currentUser) ? $currentUser : null);

$allowedRoutes = [
    'courses',
    'course',
    'checkout',
    'login',
    'register',
    'my-courses',
    'profile',
    'terms',
    'about',
    'policy',
];

$is404 = ($currentRoute !== 'home' && !in_array($currentRoute, $allowedRoutes, true));
if ($is404) {
    http_response_code(404);
}

$flashMessage = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <title><?php echo TemplateController::h(TemplateController::pageTitle($currentRoute)); ?></title>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link name="favicon" type="image/x-icon" href="/views/assets/img/icons/favicon.png" rel="shortcut icon">
        <link rel="icon" href="/views/assets/img/icons/favicon.ico">
        <link rel="apple-touch-icon" href="/views/assets/img/icons/icon.png">
        <link rel="stylesheet" href="/views/assets/css/jquery.webui-popover.min.css">
        <link rel="stylesheet" href="/views/assets/css/select2.min.css">
        <link rel="stylesheet" href="/views/assets/css/slick.css">
        <link rel="stylesheet" href="/views/assets/css/slick-theme.css">
        <link rel="stylesheet" href="/views/assets/css/fontawesome-all.min.css">
        <link rel="stylesheet" href="/views/assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="/views/assets/css/bootstrap-tagsinput.css">
        <link rel="stylesheet" href="/views/assets/css/main.css">
        <link rel="stylesheet" href="/views/assets/css/responsive.css">
        <link rel="stylesheet" href="/views/assets/css/theme-cip.css?v=3">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="/views/assets/css/toastr.css">
        <link rel="stylesheet" href="/views/assets/css/jquery.nestable.min.css">
        <script src="/views/assets/js/jquery-3.3.1.min.js"></script>
    </head>

    <body class="gray-bg">

        <?php
            include __DIR__ . '/modules/menu/menu.php';

            if (!empty($colegiadoBenefit['is_habilitado'])) {
                $colObj = $colegiadoBenefit['colegiado'];
                echo '<div style="background:#111111;color:#FFFFFF;font-size:13px;border-bottom:1px solid #27272A;" class="py-2">'
                    . '<div class="container-xl d-flex justify-content-between align-items-center flex-wrap">'
                    . '<span><i class="fas fa-award mr-2" style="color:#FFFFFF;"></i>'
                    . '<strong>Colegiado CIP Habilitado</strong> (CIP ' . TemplateController::h($colObj->cip_code_colegiado ?? '') . ' · Pago actualizado: ' . TemplateController::h($colegiadoBenefit['last_payment_date'] ?? '') . ')'
                    . ' — <span class="badge badge-light text-dark ml-1">' . (int) $colegiadoBenefit['discount_pct'] . '% DESCUENTO ACTIVO</span></span>'
                    . '<a href="/profile" class="text-white small font-weight-bold ml-2" style="text-decoration:underline;">Ver mi perfil CIP</a>'
                    . '</div></div>';
            }

            if (!empty($flashMessage)) {
                echo '<div class="container cip-flash-wrapper"><div class="alert alert-' . TemplateController::h($flashMessage['type']) . ' alert-dismissible fade show" role="alert">'
                    . TemplateController::h($flashMessage['text'])
                    . '<button type="button" class="close" data-dismiss="alert" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button></div></div>';
            }

            if ($currentRoute === 'home') {
                include __DIR__ . '/pages/home/home.php';
            } elseif (!$is404) {
                include __DIR__ . '/pages/' . $currentRoute . '/' . $currentRoute . '.php';
            } else {
                include __DIR__ . '/pages/404/404.php';
            }

            include __DIR__ . '/modules/footer/footer.php';
        ?>

        <!--=====================================
        Scripts (sin jQuery duplicado ni plugins sobrantes)
        ======================================-->
        <script src="/views/assets/js/vendor/modernizr-3.5.0.min.js"></script>
        <script src="/views/assets/js/popper.min.js"></script>
        <script src="/views/assets/js/bootstrap.min.js"></script>
        <script src="/views/assets/js/slick.min.js"></script>
        <script src="/views/assets/js/select2.min.js"></script>
        <script src="/views/assets/js/multi-step-modal.js"></script>
        <script src="/views/assets/js/jquery.webui-popover.min.js"></script>
        <script src="/views/assets/js/main.js"></script>
        <script src="/views/assets/js/toastr.min.js"></script>
        <script src="/views/assets/js/jquery.nestable.min.js" charset="utf-8"></script>
        <script src="/views/assets/js/jquery.form.min.js"></script>
        <script src="/views/assets/js/bootstrap-tagsinput.min.js"></script>
        <script src="/views/assets/js/custom.js"></script>

    </body>
</html>
