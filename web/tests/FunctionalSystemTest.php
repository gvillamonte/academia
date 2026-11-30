<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/TestSupport.php';
require_once __DIR__ . '/../../api/models/connection.php';

/**
 * 4.2.3 Pruebas Funcionales o de Sistema (Flujos E2E HTTP sobre web y api)
 */
class FunctionalSystemTest extends TestCase
{
    public function testAllMainWebRoutesRenderHttp200WithLayout(): void
    {
        $routes = ['/', '/courses', '/course', '/checkout', '/login', '/register', '/about', '/policy', '/terms'];

        foreach ($routes as $route) {
            $res = TestSupport::httpRequest('GET', TestSupport::WEB_URL . $route);
            $this->assertSame(200, $res['http_code'], "Ruta {$route} debe responder HTTP 200");
            $this->assertStringContainsString('<nav', $res['body'], "Ruta {$route} debe incluir menú de navegación");
            $this->assertStringContainsString('footer', $res['body'], "Ruta {$route} debe incluir pie de página");
        }
    }

    public function testEndToEndLoginPostFlowWithSessionAndCsrf(): void
    {
        $cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'academy_qa_login_' . uniqid() . '.txt';

        try {
            $getRes = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login', [], null, $cookieFile);
            $this->assertSame(200, $getRes['http_code']);

            preg_match('/name="csrf_token"\s+value="([a-f0-9]+)"/i', $getRes['body'], $matches);
            $this->assertNotEmpty($matches[1] ?? null, 'GET /login debe renderizar un token CSRF');

            $postRes = TestSupport::httpRequest(
                'POST',
                TestSupport::WEB_URL . '/login',
                [],
                [
                    'action_type' => 'login',
                    'csrf_token' => $matches[1],
                    'email' => 'efrain@academy.com',
                    'password' => 'password123',
                ],
                $cookieFile
            );

            $this->assertSame(200, $postRes['http_code']);
            $this->assertStringContainsString('Inicio de sesión exitoso', $postRes['body']);
        } finally {
            @unlink($cookieFile);
        }
    }

    public function testEndToEndForgotPasswordFormFlow(): void
    {
        $cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'academy_qa_forgot_' . uniqid() . '.txt';

        try {
            $getRes = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login', [], null, $cookieFile);
            preg_match('/name="csrf_token"\s+value="([a-f0-9]+)"/i', $getRes['body'], $matches);
            $this->assertNotEmpty($matches[1] ?? null, 'Token CSRF requerido');

            $postRes = TestSupport::httpRequest(
                'POST',
                TestSupport::WEB_URL . '/login',
                [],
                [
                    'action_type' => 'forgot_password',
                    'csrf_token' => $matches[1],
                    'email' => 'efrain@academy.com',
                ],
                $cookieFile
            );

            $this->assertSame(200, $postRes['http_code']);
            $this->assertStringContainsString('recibirás instrucciones para restablecer tu contraseña', $postRes['body']);
        } finally {
            @unlink($cookieFile);
        }
    }

    public function testApiRegisterAndImmediateLoginLifecycle(): void
    {
        $tempEmail = 'qa_func_' . time() . '@academy.com';
        $tempPass = 'qaPass2026';

        try {
            $regRes = TestSupport::httpRequest(
                'POST',
                TestSupport::API_URL . '/users?register=true&suffix=user',
                ['Authorization: ' . TestSupport::API_KEY],
                [
                    'name_user' => 'Usuario QA Temporal',
                    'email_user' => $tempEmail,
                    'password_user' => $tempPass,
                ]
            );
            $this->assertSame(200, $regRes['http_code'], 'Registro en API debe responder 200: ' . $regRes['body']);

            $loginRes = TestSupport::httpRequest(
                'POST',
                TestSupport::API_URL . '/users?login=true&suffix=user',
                ['Authorization: ' . TestSupport::API_KEY],
                [
                    'email_user' => $tempEmail,
                    'password_user' => $tempPass,
                ]
            );
            $this->assertSame(200, $loginRes['http_code']);
            $json = json_decode($loginRes['body'], true);
            $this->assertNotEmpty($json['results'][0]['token_user'] ?? null, 'Debe emitir JWT al nuevo usuario');
        } finally {
            $pdo = Connection::connect();
            $stmt = $pdo->prepare('DELETE FROM users WHERE email_user = :email');
            $stmt->execute([':email' => $tempEmail]);
        }
    }
}
