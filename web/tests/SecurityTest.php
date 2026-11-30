<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/TestSupport.php';

/**
 * 4.2.7 Pruebas de Seguridad y Vulnerabilidades (CSRF, XSS, Autorización API, Directory Listing)
 */
class SecurityTest extends TestCase
{
    public function testLoginRejectsCsrfTokenTampering(): void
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

            $this->assertStringContainsString('La sesión del formulario expiró', $post['body']);
        } finally {
            @unlink($cookieFile);
        }
    }

    public function testLoginEscapesXssInjectionInEmailField(): void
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

            $this->assertStringNotContainsString('<script>alert("xss")</script>', $post['body']);
            $this->assertStringContainsString('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', $post['body']);
        } finally {
            @unlink($cookieFile);
        }
    }

    public function testApiBlocksRequestsWithoutValidApiKey(): void
    {
        $noHeader = TestSupport::httpRequest('GET', TestSupport::API_URL . '/categories');
        $wrongHeader = TestSupport::httpRequest('GET', TestSupport::API_URL . '/categories', ['Authorization: clave-invalida']);

        $this->assertSame(400, $noHeader['http_code']);
        $this->assertSame(400, $wrongHeader['http_code']);
        $this->assertStringContainsString('You are not authorized', $wrongHeader['body']);
    }

    public function testDirectoryListingIsDisabledOnPublicFolders(): void
    {
        $res = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/views/');
        $this->assertStringNotContainsString('Index of /', $res['body']);
    }
}
