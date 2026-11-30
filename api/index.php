<?php

/*=============================================
Configuración y depuración de errores
=============================================*/

define('DIR', __DIR__);

require_once __DIR__ . '/config/config.php';

$isLocal = ApiConfig::get('APP_ENV', 'local') === 'local';

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', $isLocal ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', DIR . '/php_error_log');

/*=============================================
CORS y cabeceras JSON
=============================================*/

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Content-Type: application/json; charset=utf-8');

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

/*=============================================
Requerimientos y enrutador MVC
=============================================*/

require_once __DIR__ . '/controllers/routes.controller.php';

$index = new RoutesController();
$index->index();
