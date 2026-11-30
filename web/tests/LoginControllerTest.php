<?php

require_once __DIR__ . '/../controllers/template.controller.php';
require_once __DIR__ . '/../controllers/login.controller.php';

class LoginControllerTest
{
    private int $passed = 0;
    private int $failed = 0;
    /** @var string[] */
    private array $failures = [];

    private function assertTrue(bool $condition, string $message): void
    {
        if (!$condition) {
            throw new RuntimeException($message);
        }
    }

    private function assertSame($expected, $actual, string $message): void
    {
        if ($expected !== $actual) {
            throw new RuntimeException(
                $message . ' | Esperado: ' . var_export($expected, true) . ', Obtenido: ' . var_export($actual, true)
            );
        }
    }

    public function testPageTitleReturnsExpectedTitles(): void
    {
        $this->assertSame(
            'Iniciar Sesión | Academia Online',
            TemplateController::pageTitle('login'),
            'El título de /login debe coincidir'
        );
        $this->assertSame(
            'Inicio | Academia Online',
            TemplateController::pageTitle(''),
            'El título de inicio debe coincidir'
        );
        $this->assertSame(
            'Plataforma de Educación Online | Academia Online',
            TemplateController::pageTitle('ruta-inexistente'),
            'Una ruta desconocida debe devolver el título por defecto'
        );
    }

    public function testValidateCredentialsRejectsEmptyFields(): void
    {
        $result = LoginController::validateCredentials('', '');
        $this->assertTrue(!$result['valid'], 'Campos vacíos deben ser inválidos');
        $this->assertSame(2, count($result['errors']), 'Debe reportar 2 errores');
    }

    public function testValidateCredentialsRejectsInvalidEmail(): void
    {
        $result = LoginController::validateCredentials('correo-invalido', 'secreto123');
        $this->assertTrue(!$result['valid'], 'Correo inválido debe fallar');
        $this->assertSame(
            'Ingresa un correo electrónico válido.',
            $result['errors'][0],
            'Mensaje de correo inválido incorrecto'
        );
    }

    public function testValidateCredentialsRejectsShortPassword(): void
    {
        $result = LoginController::validateCredentials('usuario@academy.com', '12345');
        $this->assertTrue(!$result['valid'], 'Contraseña menor a 6 caracteres debe fallar');
        $this->assertSame(
            'La contraseña debe tener al menos 6 caracteres.',
            $result['errors'][0],
            'Mensaje de longitud mínima incorrecto'
        );
    }

    public function testValidateCredentialsAcceptsValidInputAndNormalizesEmail(): void
    {
        $result = LoginController::validateCredentials('  Alumno@Academy.COM  ', 'claveSegura2026');
        $this->assertTrue($result['valid'], 'Credenciales válidas deben pasar');
        $this->assertSame('alumno@academy.com', $result['sanitized']['email'], 'El correo debe normalizarse');
        $this->assertSame([], $result['errors'], 'No debe haber errores');
    }

    public function testValidateForgotPassword(): void
    {
        $invalid = LoginController::validateForgotPassword('no-es-correo');
        $this->assertTrue(!$invalid['valid'], 'Correo inválido en recuperación debe fallar');

        $valid = LoginController::validateForgotPassword('  USER@Academy.com ');
        $this->assertTrue($valid['valid'], 'Correo válido en recuperación debe pasar');
        $this->assertSame('user@academy.com', $valid['sanitized']['email'], 'Debe normalizar el email');
    }

    public function testCsrfTokenGenerationAndVerification(): void
    {
        $session = [];
        $token = LoginController::getCsrfToken($session);

        $this->assertTrue(strlen($token) === 64, 'El token CSRF debe tener 64 caracteres hexadecimales');
        $this->assertTrue(LoginController::verifyCsrfToken($token, $session), 'El token válido debe verificarse');
        $this->assertTrue(!LoginController::verifyCsrfToken('token-falso', $session), 'Un token falso debe rechazarse');
        $this->assertTrue(!LoginController::verifyCsrfToken(null, $session), 'Un token nulo debe rechazarse');
    }

    public function testAuthenticateSucceedsWithMockApi(): void
    {
        $capturedUrl = null;
        $capturedPayload = null;

        $mockClient = function (string $url, array $fields, array $headers) use (&$capturedUrl, &$capturedPayload): array {
            $capturedUrl = $url;
            $capturedPayload = $fields;

            return [
                'http_code' => 200,
                'body' => json_encode([
                    'status' => 200,
                    'results' => [
                        [
                            'id_user' => 1,
                            'email_user' => 'efrain@academy.com',
                            'token_user' => 'jwt.mock.token',
                        ],
                    ],
                ]),
                'error' => null,
            ];
        };

        $result = LoginController::authenticate('efrain@academy.com', 'password123', $mockClient);

        $this->assertSame('success', $result['status'], 'El login con respuesta 200 debe ser exitoso');
        $this->assertSame('http://api.academy.com/users?login=true&suffix=user', $capturedUrl, 'Endpoint API incorrecto');
        $this->assertSame('efrain@academy.com', $capturedPayload['email_user'], 'Campo email_user incorrecto');
        $this->assertSame('jwt.mock.token', $result['user']['token_user'], 'Debe retornar los datos del usuario');
    }

    public function testAuthenticateHandlesWrongPassword(): void
    {
        $mockClient = fn (): array => [
            'http_code' => 400,
            'body' => json_encode(['status' => 400, 'results' => 'Wrong password']),
            'error' => null,
        ];

        $result = LoginController::authenticate('efrain@academy.com', 'claveErronea', $mockClient);
        $this->assertSame('error', $result['status'], 'Contraseña incorrecta debe devolver error');
        $this->assertTrue(
            str_contains($result['message'], 'Contraseña incorrecta'),
            'Debe informar contraseña incorrecta'
        );
    }

    public function testAuthenticateHandlesWrongEmail(): void
    {
        $mockClient = fn (): array => [
            'http_code' => 400,
            'body' => json_encode(['status' => 400, 'results' => 'Wrong email']),
            'error' => null,
        ];

        $result = LoginController::authenticate('nadie@academy.com', 'password123', $mockClient);
        $this->assertSame('error', $result['status'], 'Email no registrado debe devolver error');
        $this->assertTrue(
            str_contains($result['message'], 'No existe una cuenta registrada'),
            'Debe informar email no registrado'
        );
    }

    public function testAuthenticateHandlesUnreachableApi(): void
    {
        $mockClient = fn (): array => [
            'http_code' => 0,
            'body' => null,
            'error' => 'Could not resolve host: api.academy.com',
        ];

        $result = LoginController::authenticate('efrain@academy.com', 'password123', $mockClient);
        $this->assertSame('error', $result['status'], 'Fallo de red debe devolver error');
        $this->assertTrue(
            str_contains($result['message'], 'api.academy.com'),
            'Debe indicar problema de conexión con api.academy.com'
        );
    }

    public function testHandleRequestProcessesForgotPasswordAndChecksCsrf(): void
    {
        $session = [];
        $token = LoginController::getCsrfToken($session);

        $invalidCsrf = LoginController::handleRequest([
            'action_type' => 'forgot_password',
            'email' => 'efrain@academy.com',
            'csrf_token' => 'invalido',
        ], null, $session);
        $this->assertSame('error', $invalidCsrf['status'], 'Debe rechazar CSRF inválido');
        $this->assertSame('forgot_password', $invalidCsrf['activeForm'], 'Debe mantener activo forgot_password');

        $validForgot = LoginController::handleRequest([
            'action_type' => 'forgot_password',
            'email' => 'efrain@academy.com',
            'csrf_token' => $token,
        ], null, $session);
        $this->assertSame('success', $validForgot['status'], 'Recuperación válida debe retornar éxito');
        $this->assertSame('forgot_password', $validForgot['activeForm'], 'Debe mantener activo forgot_password');
    }

    public function testLoginViewsRenderTitlesAndControls(): void
    {
        $csrfToken = 'test-token-123';
        $loginResult = null;

        ob_start();
        include __DIR__ . '/../views/pages/login/modules/breadcrump/breadcrump.php';
        include __DIR__ . '/../views/pages/login/modules/form/form.php';
        $html = (string) ob_get_clean();

        $this->assertTrue(str_contains($html, 'Iniciar Sesión — Usuarios Registrados'), 'Falta título H1 del login');
        $this->assertTrue(str_contains($html, 'id="login-email"'), 'Falta input login-email');
        $this->assertTrue(str_contains($html, 'id="login-password"'), 'Falta input login-password');
        $this->assertTrue(str_contains($html, 'function toggleForm('), 'Falta función JS toggleForm');
        $this->assertTrue(str_contains($html, 'href="/register"'), 'Falta enlace limpio a /register');
        $this->assertTrue(!str_contains($html, 'href="index.html"'), 'No debe quedar enlace estático index.html');
    }

    public function runAll(): int
    {
        $methods = array_filter(
            get_class_methods($this),
            fn (string $method): bool => str_starts_with($method, 'test')
        );

        echo "=== Ejecutando pruebas unitarias del módulo Login ===\n\n";

        foreach ($methods as $method) {
            try {
                $this->{$method}();
                $this->passed++;
                echo "[PASS] {$method}\n";
            } catch (Throwable $e) {
                $this->failed++;
                $this->failures[] = "{$method}: {$e->getMessage()}";
                echo "[FAIL] {$method} -> {$e->getMessage()}\n";
            }
        }

        echo "\nResumen: {$this->passed} aprobadas, {$this->failed} fallidas.\n";

        return $this->failed === 0 ? 0 : 1;
    }
}
