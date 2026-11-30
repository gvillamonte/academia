<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/TestSupport.php';
require_once __DIR__ . '/../../api/models/connection.php';

/**
 * 4.2.1 Pruebas Unitarias — Componentes base de la API (Connection)
 */
class ApiUnitTest extends TestCase
{
    public function testInfoDatabaseReturnsExpectedConfiguration(): void
    {
        $info = Connection::infoDatabase();
        $this->assertSame('DBAcademiaCip', $info['database'], 'Nombre de BD esperado DBAcademiaCip');
        $this->assertSame('root', $info['user'], 'Usuario de BD esperado root');
    }

    public function testJwtPayloadStructureAndExpiration(): void
    {
        $before = time();
        $payload = Connection::jwt(7, 'qa@academy.com');

        $this->assertSame(7, $payload['data']['id'], 'ID en JWT incorrecto');
        $this->assertSame('qa@academy.com', $payload['data']['email'], 'Email en JWT incorrecto');
        $this->assertSame(86400, $payload['exp'] - $payload['iat'], 'El token JWT debe expirar en 24 horas (86400s)');
        $this->assertGreaterThanOrEqual($before, $payload['iat'], 'Timestamp iat inválido');
    }

    public function testApiKeyIsConfiguredAndNonEmpty(): void
    {
        $key = Connection::apikey();
        $this->assertIsString($key);
        $this->assertGreaterThanOrEqual(16, strlen($key), 'La API Key debe tener al menos 16 caracteres');
    }
}
