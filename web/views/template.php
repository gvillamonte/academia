<?php

/*=============================================
Capturar las rutas de la URL
=============================================*/

$routesArray = explode("/", $_SERVER["REQUEST_URI"]);

array_shift($routesArray);

foreach ($routesArray as $key => $value) {
    $routesArray[$key] = preg_replace('/\.php$/', '', explode("?", $value)[0]);
}

$currentRoute = $routesArray[0] ?? '';
$pageTitle = TemplateController::pageTitle($currentRoute);

?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
        <meta
            http-equiv="Content-Type"
            content="text/html; charset=UTF-8"
        >
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1"
        >

        <!-- <base href="views/"> -->

        <link name="favicon" type="image/x-icon" href="/views/assets/img/icons/favicon.png" rel="shortcut icon">
        <link rel="favicon" href="/views/assets/img/icons/favicon.ico">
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
        <!-- <link href="css" rel="stylesheet"> -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,400i,600,700" rel="stylesheet">
        <link rel="stylesheet" href="/views/assets/css/toastr.css">
        <link rel="stylesheet" href="/views/assets/css/jquery.nestable.min.css">
        <script src="/views/assets/js/jquery-3.3.1.min.js"></script>

    </head>

    <body
        class="gray-bg"
        cz-shortcut-listen="true"
    >

        <?php
            include "modules/menu/menu.php";

            if (!empty($routesArray[0])) {

                if (
                    $routesArray[0] == "courses" ||
                    $routesArray[0] == "course" ||
                    $routesArray[0] == "checkout" ||
                    $routesArray[0] == "login" ||
                    $routesArray[0] == "register" ||
                    $routesArray[0] == "terms" ||
                    $routesArray[0] == "about" ||
                    $routesArray[0] == "policy"
                ) {

                    include "pages/" . $routesArray[0] . "/" . $routesArray[0] . ".php";

                }else{
                    include "pages/home/home.php";
                }

            } else {

                include "pages/home/home.php";

            }

            include "modules/footer/footer.php";

        ?>

        <!--=====================================
        Scripts
        ======================================-->

        <script src="/views/assets/js/vendor/modernizr-3.5.0.min.js"></script>
        <script src="/views/assets/js/vendor/jquery-3.2.1.min.js"></script>
        <script src="/views/assets/js/popper.min.js"></script>
        <script src="/views/assets/js/bootstrap.min.js"></script>
        <script src="/views/assets/js/slick.min.js"></script>
        <script src="/views/assets/js/select2.min.js"></script>
        <script src="/views/assets/js/tinymce.min.js"></script>
        <script src="/views/assets/js/multi-step-modal.js"></script>
        <script src="/views/assets/js/jquery.webui-popover.min.js"></script>
        <script src="/views/assets/js/O7BMTay5.js"></script>
        <script src="/views/assets/js/main.js"></script>
        <script src="/views/assets/js/toastr.min.js"></script>
        <script
            src="/views/assets/js/jquery.nestable.min.js"
            charset="utf-8"
        ></script>
        <script
            src="/views/assets/js/jquery.form.min.js"
            integrity="sha384-FzT3vTVGXqf7wRfy8k4BiyzvbNfeYjK+frTVqZeNDFl8woCbF0CYG6g2fMEFFo/i"
            crossorigin="anonymous"
        ></script>
        <script src="/views/assets/js/bootstrap-tagsinput.min.js"></script>
        <script src="/views/assets/js/custom.js"></script>

    </body>

</html>
