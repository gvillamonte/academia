<?php
// Prueba Unitaria 2: Payload JWT (24 horas) y API Key (Connection)
require_once __DIR__ . '/../api/models/connection.php';

// 1. Validar configuracion de base de datos (DBAcademiaCip)
$db = Connection::infoDatabase();
assert(strtolower($db['database']) === 'dbacademiacip', 'BD debe ser DBAcademiaCip');

// 2. Validar estructura y vigencia exacta de 24 horas (86,400 s) del JWT
$payload = Connection::jwt(15, 'colegiado@academiacip.com');
assert(isset($payload['iat'], $payload['exp'], $payload['data']), 'Faltan campos en JWT');
assert(($payload['exp'] - $payload['iat']) === 86400, 'Vigencia JWT debe ser 86,400 s (24 h)');
assert($payload['data']['id'] === 15, 'ID de usuario en JWT incorrecto');
assert($payload['data']['email'] === 'colegiado@academiacip.com', 'Email en JWT incorrecto');

// 3. Validar clave apikey()
$apiKey = Connection::apikey();
assert(is_string($apiKey) && strlen($apiKey) >= 32, 'API Key invalida');

echo "[PASS] Prueba Unitaria 2 - Connection (DBAcademiaCip, JWT 24h y apikey) aprobada.\n";
