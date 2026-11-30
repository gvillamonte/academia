<?php
// Prueba Unitaria 1: Validacion de credenciales y token CSRF (LoginController)
require_once __DIR__ . '/../web/controllers/login.controller.php';

// 1. Validacion y normalizacion de credenciales
$validacion = LoginController::validateCredentials('  Alumno@Academy.COM  ', 'claveSegura2026');
assert($validacion['valid'] === true, 'Las credenciales validas deben aprobar');
assert($validacion['sanitized']['email'] === 'alumno@academy.com', 'Debe normalizar el correo');

// 2. Rechazo de contrasena corta (< 6 caracteres)
$corta = LoginController::validateCredentials('alumno@academy.com', '12345');
assert($corta['valid'] === false, 'Debe rechazar contrasenas menores a 6 caracteres');

// 3. Generacion y verificacion estricta de token CSRF (hash_equals)
$session = [];
$token = LoginController::getCsrfToken($session);
assert(strlen($token) === 64, 'El token CSRF debe tener 64 caracteres');
assert(LoginController::verifyCsrfToken($token, $session) === true, 'Token valido debe aprobar');
assert(LoginController::verifyCsrfToken('token-falso', $session) === false, 'Token falso debe fallar');

echo "[PASS] Prueba Unitaria 1 - LoginController (credenciales y CSRF) aprobada.\n";
