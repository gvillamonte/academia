<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$respond = static function (int $status, string $message): void {
    http_response_code($status);
    echo json_encode([
        'success' => $status >= 200 && $status < 300,
        'message' => $message,
    ], JSON_UNESCAPED_UNICODE);
    exit;
};

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    $respond(405, 'Este endpoint solo acepta solicitudes POST.');
}

$email = strtolower(trim((string) ($_POST['email_user'] ?? '')));
$password = (string) ($_POST['password_user'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $respond(422, 'Introduce un correo electrónico válido.');
}

if (trim($password) === '') {
    $respond(422, 'Introduce tu contraseña.');
}

$projectRoot = dirname(__DIR__, 2);
require_once $projectRoot . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'environment.php';

try {
    Environment::load(dirname(__DIR__));
} catch (RuntimeException $exception) {
    error_log('Login endpoint could not load web environment: ' . $exception->getMessage());
    $respond(500, 'No se pudo cargar la configuración de autenticación de la web.');
}

$apiKey = getenv('API_KEY');
if ($apiKey === false || trim($apiKey) === '') {
    $respond(503, 'Falta configurar API_KEY en web/.env para conectar el inicio de sesión.');
}

if (!function_exists('curl_init')) {
    error_log('Login endpoint requires the PHP cURL extension.');
    $respond(503, 'El servicio de autenticación no está disponible en este servidor.');
}

$curl = curl_init('http://api.academy.com/users?login=true&suffix=user');
if ($curl === false) {
    $respond(503, 'No se pudo iniciar la conexión con el servicio de autenticación.');
}

curl_setopt_array($curl, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'email_user' => $email,
        'password_user' => $password,
    ]),
    CURLOPT_HTTPHEADER => [
        'Accept: application/json',
        'Content-Type: application/x-www-form-urlencoded',
        'Authorization: ' . trim($apiKey),
    ],
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_TIMEOUT => 12,
]);

$apiResponse = curl_exec($curl);
$curlError = curl_error($curl);
$apiHttpStatus = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
curl_close($curl);

if ($apiResponse === false) {
    error_log('Login API request failed: ' . $curlError);
    $respond(502, 'No se pudo conectar con la API de autenticación.');
}

$apiResult = json_decode($apiResponse, true);
if (!is_array($apiResult)) {
    error_log('Login API returned a non-JSON response (HTTP ' . $apiHttpStatus . ').');
    $respond(503, 'La API no pudo completar el inicio de sesión. Revisa la conexión y el esquema de la base de datos.');
}

$apiStatus = (int) ($apiResult['status'] ?? $apiHttpStatus);
$apiMessage = is_string($apiResult['results'] ?? null)
    ? strtolower($apiResult['results'])
    : '';

if (str_contains($apiMessage, 'wrong email') || str_contains($apiMessage, 'wrong password')) {
    $respond(401, 'Correo o contraseña incorrectos.');
}

if (str_contains($apiMessage, 'not authorized')) {
    $respond(503, 'La API rechazó la clave de la web. Revisa API_KEY en web/.env.');
}

if (str_contains($apiMessage, 'fields in the form')) {
    $respond(503, 'La API no reconoce los campos de usuario. Revisa la tabla y el esquema de la base de datos.');
}

if ($apiStatus === 200 && $apiHttpStatus >= 200 && $apiHttpStatus < 300) {
    $respond(200, 'Inicio de sesión correcto.');
}

if ($apiHttpStatus >= 500 || $apiStatus >= 500) {
    $respond(503, 'La API o la base de datos no están disponibles en este momento.');
}

$respond(502, 'La API rechazó el inicio de sesión. Revisa su configuración y vuelve a intentarlo.');
