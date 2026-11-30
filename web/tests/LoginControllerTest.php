<?php

require_once __DIR__ . '/../controllers/template.controller.php';
require_once __DIR__ . '/../controllers/login.controller.php';

class LoginControllerTest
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

    public function testValidateCredentialsRejectsEmptyFields(): void
    {
        $result = LoginController::validateCredentials('', '');
        $this->assertTrue(!$result['valid'], 'Campos vacíos deben ser inválidos');
        $this->assertSame(2, count($result['errors']), 'Debe reportar 2 errores obligatorios');
        $this->assertSame('El correo electrónico es obligatorio.', $result['errors'][0], 'Debe reportar correo obligatorio');
        $this->assertSame('La contraseña es obligatoria.', $result['errors'][1], 'Debe reportar contraseña obligatoria');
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
        $this->assertSame('alumno@academy.com', $result['sanitized']['email'], 'El correo debe normalizarse con trim/strtolower');
        $this->assertSame('claveSegura2026', $result['sanitized']['password'], 'La contraseña debe conservarse');
        $this->assertSame([], $result['errors'], 'No debe haber errores');
    }

    public function testValidateForgotPassword(): void
    {
        $empty = LoginController::validateForgotPassword('   ');
        $this->assertTrue(!$empty['valid'], 'Correo vacío en recuperación debe fallar');

        $invalid = LoginController::validateForgotPassword('no-es-correo');
        $this->assertTrue(!$invalid['valid'], 'Correo inválido en recuperación debe fallar');

        $valid = LoginController::validateForgotPassword('  USER@Academy.com ');
        $this->assertTrue($valid['valid'], 'Correo válido en recuperación debe pasar');
        $this->assertSame('user@academy.com', $valid['sanitized']['email'], 'Debe normalizar el email con trim/strtolower');
    }

    public function testCsrfTokenGenerationAndVerification(): void
    {
        $session = [];
        $token = LoginController::getCsrfToken($session);
        $sameToken = LoginController::getCsrfToken($session);

        $this->assertSame(64, strlen($token), 'El token CSRF debe tener 64 caracteres hexadecimales');
        $this->assertTrue((bool) preg_match('/^[a-f0-9]{64}$/', $token), 'El token CSRF debe ser hexadecimal');
        $this->assertSame($token, $sameToken, 'Debe reutilizar el token vigente en sesión');
        $this->assertTrue(LoginController::verifyCsrfToken($token, $session), 'El token válido debe verificarse con hash_equals');
        $this->assertTrue(!LoginController::verifyCsrfToken(strtoupper($token), $session), 'Debe rechazar token con distinta capitalización');
        $this->assertTrue(!LoginController::verifyCsrfToken('token-falso', $session), 'Un token falso debe rechazarse');
        $this->assertTrue(!LoginController::verifyCsrfToken(null, $session), 'Un token nulo debe rechazarse');
        $this->assertTrue(!LoginController::verifyCsrfToken($token, []), 'Debe rechazarse si no existe token en sesión');
    }

    public function testAuthenticateSucceedsWithMockApi(): void
    {
        $capturedUrl = null;
        $capturedPayload = null;
        $capturedHeaders = null;

        $mockClient = function (string $url, array $fields, array $headers) use (&$capturedUrl, &$capturedPayload, &$capturedHeaders): array {
            $capturedUrl = $url;
            $capturedPayload = $fields;
            $capturedHeaders = $headers;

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

        $result = LoginController::authenticate('  Efrain@Academy.COM ', 'password123', $mockClient);

        $this->assertSame('success', $result['status'], 'El login con respuesta HTTP 200 debe ser exitoso');
        $this->assertSame('http://api.academy.com/users?login=true&suffix=user', $capturedUrl, 'Endpoint API incorrecto');
        $this->assertSame('efrain@academy.com', $capturedPayload['email_user'], 'Campo email_user debe viajar normalizado');
        $this->assertSame('password123', $capturedPayload['password_user'], 'Campo password_user incorrecto');
        $this->assertTrue(
            is_array($capturedHeaders) && str_starts_with($capturedHeaders[0] ?? '', 'Authorization: '),
            'Debe enviar cabecera Authorization'
        );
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
        $this->assertSame('error', $result['status'], 'HTTP 400 Wrong password debe devolver error');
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
        $this->assertSame('error', $result['status'], 'HTTP 400 Wrong email debe devolver error');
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

    public function testHandleRequestProcessesLoginAndForgotPasswordWithCsrf(): void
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
            'email' => '  Efrain@Academy.COM ',
            'csrf_token' => $token,
        ], null, $session);
        $this->assertSame('success', $validForgot['status'], 'Recuperación válida debe retornar éxito');
        $this->assertSame('efrain@academy.com', $validForgot['email'], 'Debe devolver email normalizado');
        $this->assertSame('forgot_password', $validForgot['activeForm'], 'Debe mantener activo forgot_password');

        $mockOk = fn (): array => [
            'http_code' => 200,
            'body' => json_encode([
                'status' => 200,
                'results' => [['id_user' => 7, 'email_user' => 'efrain@academy.com']],
            ]),
            'error' => null,
        ];

        $validLogin = LoginController::handleRequest([
            'action_type' => 'login',
            'email' => 'efrain@academy.com',
            'password' => 'secreto123',
            'csrf_token' => $token,
        ], $mockOk, $session);
        $this->assertSame('success', $validLogin['status'], 'Login con CSRF válido y mock 200 debe retornar éxito');
        $this->assertSame('login', $validLogin['activeForm'], 'Debe mantener activo login');
        $this->assertSame(7, $validLogin['user']['id_user'], 'Debe retornar el usuario autenticado');
    }

    public function testLoginViewsRenderTitlesAndControls(): void
    {
        $authAlert = null;
        $_POST = [];
        $_GET = [];

        ob_start();
        include __DIR__ . '/../views/pages/login/modules/breadcrumb/breadcrumb.php';
        include __DIR__ . '/../views/pages/login/modules/form/form.php';
        $html = (string) ob_get_clean();

        $this->assertTrue(str_contains($html, '<h1 class="category-name">Acceso de usuarios</h1>'), 'Falta título H1 del login');
        $this->assertTrue(str_contains($html, 'id="login-email"'), 'Falta input login-email');
        $this->assertTrue(str_contains($html, 'id="login-password"'), 'Falta input login-password');
        $this->assertTrue(str_contains($html, 'id="forgot-email"'), 'Falta input forgot-email');
        $this->assertTrue(str_contains($html, "onclick=\"toggleForm('forgot_password')\""), 'Falta control JS toggleForm(forgot_password)');
        $this->assertTrue(str_contains($html, "onclick=\"toggleForm('login')\""), 'Falta control JS toggleForm(login)');
        $this->assertTrue(str_contains($html, 'href="/register"'), 'Falta enlace limpio a /register');
        $this->assertTrue(!str_contains($html, 'href="index.html"'), 'No debe quedar enlace estático index.html');
    }

    public function getSummary(): array
    {
        return [
            'suite' => 'LoginController (web/controllers/login.controller.php)',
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

        echo "=== [Suite 1] Pruebas Unitarias: LoginController (web/controllers/login.controller.php) ===\n";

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
