<?php

require_once __DIR__ . '/TestSupport.php';
require_once __DIR__ . '/../../api/models/connection.php';

/**
 * 4.2.3 Pruebas Funcionales o de Sistema (Flujos E2E HTTP sobre web y api)
 */
class FunctionalSystemTest
{
    public function testAllMainWebRoutesRenderHttp200WithLayout(): string
    {
        $routes = ['/', '/courses', '/course', '/checkout', '/login', '/register', '/about', '/policy', '/terms'];

        foreach ($routes as $route) {
            $res = TestSupport::httpRequest('GET', TestSupport::WEB_URL . $route);
            TestSupport::assertSame(200, $res['http_code'], "Ruta {$route} debe responder HTTP 200");
            TestSupport::assertTrue(str_contains($res['body'], '<nav'), "Ruta {$route} debe incluir menú de navegación");
            TestSupport::assertTrue(str_contains($res['body'], 'footer'), "Ruta {$route} debe incluir pie de página");
        }

        return count($routes) . ' rutas validadas';
    }

    public function testEndToEndLoginPostFlowWithSessionAndCsrf(): string
    {
        $cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'academy_qa_login_' . uniqid() . '.txt';

        try {
            $getRes = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login', [], null, $cookieFile);
            TestSupport::assertSame(200, $getRes['http_code'], 'GET /login debe devolver 200');

            preg_match('/name="csrf_token"\s+value="([a-f0-9]+)"/i', $getRes['body'], $matches);
            TestSupport::assertTrue(!empty($matches[1]), 'GET /login debe renderizar un token CSRF');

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

            TestSupport::assertSame(200, $postRes['http_code'], 'POST /login debe devolver 200');
            TestSupport::assertTrue(
                str_contains($postRes['body'], 'Inicio de sesión exitoso'),
                'POST /login con credenciales válidas debe mostrar mensaje de éxito'
            );

            return 'Flujo GET->CSRF->POST->API OK';
        } finally {
            @unlink($cookieFile);
        }
    }

    public function testEndToEndForgotPasswordFormFlow(): string
    {
        $cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'academy_qa_forgot_' . uniqid() . '.txt';

        try {
            $getRes = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login', [], null, $cookieFile);
            preg_match('/name="csrf_token"\s+value="([a-f0-9]+)"/i', $getRes['body'], $matches);
            TestSupport::assertTrue(!empty($matches[1]), 'Token CSRF requerido');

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

            TestSupport::assertSame(200, $postRes['http_code'], 'POST forgot_password debe responder 200');
            TestSupport::assertTrue(
                str_contains($postRes['body'], 'recibirás instrucciones para restablecer tu contraseña'),
                'Debe mostrar confirmación de recuperación'
            );

            return 'Recuperación procesada';
        } finally {
            @unlink($cookieFile);
        }
    }

    public function testApiRegisterAndImmediateLoginLifecycle(): string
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
            TestSupport::assertSame(200, $regRes['http_code'], 'Registro en API debe responder 200: ' . $regRes['body']);

            $loginRes = TestSupport::httpRequest(
                'POST',
                TestSupport::API_URL . '/users?login=true&suffix=user',
                ['Authorization: ' . TestSupport::API_KEY],
                [
                    'email_user' => $tempEmail,
                    'password_user' => $tempPass,
                ]
            );
            TestSupport::assertSame(200, $loginRes['http_code'], 'Login inmediato tras registro debe responder 200');
            $json = json_decode($loginRes['body'], true);
            TestSupport::assertTrue(!empty($json['results'][0]['token_user']), 'Debe emitir JWT al nuevo usuario');

            return 'Registro + Login + Limpieza BD OK';
        } finally {
            $pdo = Connection::connect();
            $stmt = $pdo->prepare('DELETE FROM users WHERE email_user = :email');
            $stmt->execute([':email' => $tempEmail]);
        }
    }
}
