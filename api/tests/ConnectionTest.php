<?php

require_once __DIR__ . '/../models/connection.php';

class ConnectionTest
{
    private int $passed = 0;
    private int $failed = 0;
    private int $assertions = 0;
    /** @var string[] */
    private array $failures = [];

    private function assertTrue(bool $condition, string $message): void
    {
        $this->assertions++;
        if (!$condition) {
            throw new RuntimeException($message);
        }
    }

    private function assertSame($expected, $actual, string $message): void
    {
        $this->assertions++;
        if ($expected !== $actual) {
            throw new RuntimeException(
                $message . ' | Esperado: ' . var_export($expected, true) . ', Obtenido: ' . var_export($actual, true)
            );
        }
    }

    public function testInfoDatabaseReturnsExpectedConfiguration(): void
    {
        $info = Connection::infoDatabase();

        $this->assertTrue(is_array($info), 'infoDatabase() debe devolver un arreglo');
        foreach (['host', 'port', 'database', 'user', 'pass'] as $key) {
            $this->assertTrue(array_key_exists($key, $info), "Falta la clave '{$key}' en infoDatabase()");
        }

        $this->assertSame(
            'dbacademiacip',
            strtolower((string) $info['database']),
            'El nombre de la base de datos debe corresponder a DBAcademiaCip'
        );
        $this->assertTrue(trim((string) $info['host']) !== '', 'El host de BD no debe estar vacío');
        $this->assertTrue(ctype_digit((string) $info['port']), 'El puerto de BD debe ser numérico');
        $this->assertTrue(trim((string) $info['user']) !== '', 'El usuario de BD no debe estar vacío');
    }

    public function testJwtPayloadStructureAndExact24HourValidity(): void
    {
        $before = time();
        $payload = Connection::jwt(15, 'colegiado@academiacip.com');
        $after = time();

        $this->assertTrue(is_array($payload), 'Connection::jwt() debe devolver un arreglo');
        $this->assertTrue(isset($payload['iat'], $payload['exp'], $payload['data']), 'El payload JWT debe incluir iat, exp y data');
        $this->assertTrue(is_int($payload['iat']), 'iat debe ser un entero Unix timestamp');
        $this->assertTrue(is_int($payload['exp']), 'exp debe ser un entero Unix timestamp');
        $this->assertTrue($payload['iat'] >= $before && $payload['iat'] <= $after, 'iat debe corresponder al tiempo actual');

        $ttlSeconds = $payload['exp'] - $payload['iat'];
        $this->assertSame(86400, $ttlSeconds, 'La vigencia del JWT debe ser exactamente de 24 horas (86,400 s)');

        $this->assertTrue(is_array($payload['data']), 'data del payload JWT debe ser un arreglo');
        $this->assertSame(15, $payload['data']['id'], 'data.id debe coincidir con el ID del usuario');
        $this->assertSame('colegiado@academiacip.com', $payload['data']['email'], 'data.email debe coincidir con el correo del usuario');
    }

    public function testApikeyReturnsValidConfiguredKey(): void
    {
        $apiKey = Connection::apikey();

        $this->assertTrue(is_string($apiKey), 'apikey() debe retornar una cadena');
        $this->assertTrue(strlen($apiKey) >= 32, 'apikey() debe tener al menos 32 caracteres');
        $this->assertTrue(!preg_match('/\s/', $apiKey), 'apikey() no debe contener espacios en blanco');
        $this->assertSame(
            'sfgfgdfhdfhdgfhrtwertwedsfasdfasde',
            $apiKey,
            'apikey() debe coincidir con la clave configurada en la plataforma'
        );
    }

    public function testGetColumnsDataRejectsInvalidTableNameInIsolation(): void
    {
        $result = Connection::getColumnsData('users; DROP TABLE users;--', ['id_user']);
        $this->assertSame(
            null,
            $result,
            'getColumnsData() debe rechazar nombres de tabla inválidos sin consultar la BD'
        );
    }

    public function getSummary(): array
    {
        return [
            'suite' => 'Connection (api/models/connection.php)',
            'passed' => $this->passed,
            'failed' => $this->failed,
            'assertions' => $this->assertions,
            'failures' => $this->failures,
        ];
    }

    public function runAll(): int
    {
        $this->passed = 0;
        $this->failed = 0;
        $this->assertions = 0;
        $this->failures = [];

        $methods = array_filter(
            get_class_methods($this),
            fn (string $method): bool => str_starts_with($method, 'test')
        );

        echo "=== [Suite 3] Pruebas Unitarias: Connection (api/models/connection.php) ===\n";

        foreach ($methods as $method) {
            try {
                $this->{$method}();
                $this->passed++;
                echo "  [PASS] {$method}\n";
            } catch (Throwable $e) {
                $this->failed++;
                $this->failures[] = "{$method}: {$e->getMessage()}";
                echo "  [FAIL] {$method} -> {$e->getMessage()}\n";
            }
        }

        echo "  Subtotal: {$this->passed} aprobadas, {$this->failed} fallidas ({$this->assertions} aserciones).\n\n";

        return $this->failed === 0 ? 0 : 1;
    }
}
