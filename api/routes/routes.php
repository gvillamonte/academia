<?php

require_once __DIR__ . '/../models/connection.php';
require_once __DIR__ . '/../controllers/get.controller.php';

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$routesArray = array_values(array_filter(explode('/', (string) $requestPath)));

/*=============================================
Cuando se consulta la raíz de la API (estado)
=============================================*/

if (count($routesArray) === 0) {
    $dbStatus = 'conectada';
    try {
        Connection::connect()->query('SELECT 1');
    } catch (Throwable $e) {
        $dbStatus = 'error';
    }

    $json = array(
        'status' => 200,
        'service' => 'API RESTful Academia CIP',
        'version' => '1.0',
        'database' => Connection::infoDatabase()['database'],
        'db_status' => $dbStatus,
        'endpoints' => array(
            '/categories',
            '/subcategories',
            '/instructors',
            '/courses',
            '/sections',
            '/lessons',
            '/attachments',
            '/users',
            '/colegiados',
            '/enrollments',
            '/coupons',
            '/reviews',
            '/certificates',
            '/orders',
            '/sales',
            '/questions',
            '/relations',
        ),
    );

    echo json_encode($json, http_response_code(200));
    return;
}

/*=============================================
Cuando sí se hace una petición a un recurso
=============================================*/

if (count($routesArray) === 1 && isset($_SERVER['REQUEST_METHOD'])) {
    $table = $routesArray[0];

    /*=============================================
    Validar llave secreta (API Key)
    =============================================*/

    $authHeader = Connection::getAuthorizationHeader();

    if ($authHeader === null || $authHeader !== Connection::apikey()) {
        if (!in_array($table, Connection::publicAccess(), true)) {
            $json = array(
                'status' => 400,
                'results' => 'No está autorizado para realizar esta solicitud',
            );

            echo json_encode($json, http_response_code(400));
            return;
        } else {
            $response = new GetController();
            $response->getData($table, '*', null, null, null, null);
            return;
        }
    }

    /*=============================================
    Despacho por método HTTP
    =============================================*/

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        include __DIR__ . '/services/get.php';
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        include __DIR__ . '/services/post.php';
    } elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
        include __DIR__ . '/services/put.php';
    } elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        include __DIR__ . '/services/delete.php';
    }
    return;
}

$json = array(
    'status' => 404,
    'results' => 'Recurso no encontrado',
);

echo json_encode($json, http_response_code(404));
