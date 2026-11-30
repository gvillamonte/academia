<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*=============================================
Configuración y depuración de errores
=============================================*/
define('DIR', __DIR__);

require_once __DIR__ . '/config/config.php';

$isLocal = WebConfig::get('APP_ENV', 'local') === 'local';
ini_set('display_errors', $isLocal ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', DIR . '/php_error_log');

/*=============================================
Requerimientos MVC
=============================================*/
require_once __DIR__ . '/controllers/template.controller.php';

/*=============================================
Plantilla Principal
=============================================*/
$index = new TemplateController();
$index->index();
