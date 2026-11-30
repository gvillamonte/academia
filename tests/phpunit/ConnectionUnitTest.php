<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../api/models/connection.php';

final class ConnectionUnitTest extends TestCase
{
    public function testConfiguracionBdJwt24HorasYApiKey(): void
    {
        // 1. Configuración de base de datos (DBAcademiaCip)
        $db = Connection::infoDatabase();
        $this->assertSame('dbacademiacip', strtolower($db['database']));

        // 2. Estructura y vigencia exacta de 24 horas (86,400 s) del payload JWT
        $payload = Connection::jwt(15, 'colegiado@academiacip.com');
        $this->assertArrayHasKey('iat', $payload);
        $this->assertArrayHasKey('exp', $payload);
        $this->assertSame(86400, $payload['exp'] - $payload['iat']);
        $this->assertSame(15, $payload['data']['id']);
        $this->assertSame('colegiado@academiacip.com', $payload['data']['email']);

        // 3. Validación de la clave apikey()
        $apiKey = Connection::apikey();
        $this->assertIsString($apiKey);
        $this->assertGreaterThanOrEqual(32, strlen($apiKey));
    }
}
