<?php

require_once __DIR__ . '/TestSupport.php';
require_once __DIR__ . '/../../api/models/connection.php';

/**
 * 4.2.1 Pruebas Unitarias — Componentes base de la API (Connection)
 */
class ApiUnitTest
{
    public function testInfoDatabaseReturnsExpectedConfiguration(): string
    {
        $info = Connection::infoDatabase();
        TestSupport::assertSame('DBAcademiaCip', $info['database'], 'Nombre de BD esperado DBAcademiaCip');
        TestSupport::assertSame('root', $info['user'], 'Usuario de BD esperado root');

        return 'BD=DBAcademiaCip';
    }

    public function testJwtPayloadStructureAndExpiration(): string
    {
        $before = time();
        $payload = Connection::jwt(7, 'qa@academy.com');

        TestSupport::assertSame(7, $payload['data']['id'], 'ID en JWT incorrecto');
        TestSupport::assertSame('qa@academy.com', $payload['data']['email'], 'Email en JWT incorrecto');
        TestSupport::assertTrue(
            ($payload['exp'] - $payload['iat']) === 86400,
            'El token JWT debe expirar exactamente en 24 horas (86400s)'
        );
        TestSupport::assertTrue($payload['iat'] >= $before, 'Timestamp iat inválido');

        return 'exp=24h';
    }

    public function testApiKeyIsConfiguredAndNonEmpty(): string
    {
        $key = Connection::apikey();
        TestSupport::assertTrue(is_string($key) && strlen($key) >= 16, 'La API Key debe tener al menos 16 caracteres');

        return 'len=' . strlen($key);
    }
}
