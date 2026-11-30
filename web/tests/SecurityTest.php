<?php

require_once __DIR__ . '/TestSupport.php';

/**
 * 4.2.7 Pruebas de Seguridad y Vulnerabilidades (CSRF, XSS, Autorización API, Directory Listing)
 */
class SecurityTest
{
    public function testLoginRejectsCsrfTokenTampering(): string
    {
        $cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'academy_sec_csrf_' . uniqid() . '.txt';

        try {
            TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login', [], null, $cookieFile);
            $post = TestSupport::httpRequest(
                'POST',
                TestSupport::WEB_URL . '/login',
                [],
                [
                    'action_type' => 'login',
                    'csrf_token' => 'token-forjado-por-atacante',
                    'email' => 'efrain@academy.com',
                    'password' => 'password123',
                ],
                $cookieFile
            );

            TestSupport::assertTrue(
                str_contains($post['body'], 'La sesión del formulario expiró'),
                'El login debe bloquear solicitudes con token CSRF alterado'
            );

            return 'CSRF bloqueado';
        } finally {
            @unlink($cookieFile);
        }
    }

    public function testLoginEscapesXssInjectionInEmailField(): string
    {
        $cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'academy_sec_xss_' . uniqid() . '.txt';
        $payload = '"><script>alert("xss")</script>';

        try {
            $get = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login', [], null, $cookieFile);
            preg_match('/name="csrf_token"\s+value="([a-f0-9]+)"/i', $get['body'], $m);

            $post = TestSupport::httpRequest(
                'POST',
                TestSupport::WEB_URL . '/login',
                [],
                [
                    'action_type' => 'login',
                    'csrf_token' => $m[1] ?? '',
                    'email' => $payload,
                    'password' => 'password123',
                ],
                $cookieFile
            );

            TestSupport::assertTrue(
                !str_contains($post['body'], '<script>alert("xss")</script>'),
                'Vulnerabilidad XSS: el payload se reflejó sin escapar'
            );
            TestSupport::assertTrue(
                str_contains($post['body'], '&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;'),
                'El payload debe reflejarse escapado con htmlspecialchars'
            );

            return 'XSS mitigado con htmlspecialchars';
        } finally {
            @unlink($cookieFile);
        }
    }

    public function testApiBlocksRequestsWithoutValidApiKey(): string
    {
        $noHeader = TestSupport::httpRequest('GET', TestSupport::API_URL . '/categories');
        $wrongHeader = TestSupport::httpRequest('GET', TestSupport::API_URL . '/categories', ['Authorization: clave-invalida']);

        TestSupport::assertSame(400, $noHeader['http_code'], 'API sin Authorization debe responder 400');
        TestSupport::assertSame(400, $wrongHeader['http_code'], 'API con Authorization inválida debe responder 400');
        TestSupport::assertTrue(
            str_contains($wrongHeader['body'], 'You are not authorized'),
            'API debe rechazar explícitamente credenciales inválidas'
        );

        return 'Sin API Key / API Key inválida -> HTTP 400';
    }

    public function testDirectoryListingIsDisabledOnPublicFolders(): string
    {
        $res = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/views/');
        TestSupport::assertTrue(
            !str_contains($res['body'], 'Index of /'),
            'Vulnerabilidad: listado de directorios Apache habilitado en /views/'
        );

        return 'Options -Indexes activo (HTTP ' . $res['http_code'] . ')';
    }
}
